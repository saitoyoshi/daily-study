#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  int cnt = 0;
  scanf("%d",&n);
  char s[10];
  for (int i=0;i<n;i++) {
	scanf("%s",s);
	if (s[1] == 'w') {
		cnt++;
	} else {
		cnt = 0;
	}
	if (cnt >= 2 && i != n-1) {
		puts("No");
		return 0;
	}
  }
  puts("Yes");
  return 0;
}
