#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  scanf("%d", &n);
  int t;
  int cnt = 0;
  for (int i = 0;i <n-1; i++) {
	scanf("%d",&t);
	cnt += t;
  }
  printf("%d\n",-cnt);
  return 0;
}
