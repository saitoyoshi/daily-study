#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,s;
  int before = 0;
  scanf("%d %d",&n,&s);
  for (int i = 0; i < n; i++) {
	int t;
	scanf("%d", &t);
	if (t - before >= s + 0.5) {
		puts("No");
		return 0;
	}
	before = t;
  }
  puts("Yes");
  return 0;
}
