#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,a,b;
  int cnt = 0;
  scanf("%d", &n);
  for(int i = 0; i <n ; i++) {
	scanf("%d %d", &a, &b);
	if (a < b) {
		cnt++;
	}
  }
  printf("%d\n", cnt);
  return 0;
}
